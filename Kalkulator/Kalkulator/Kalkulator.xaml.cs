using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Data;
using System.Windows.Documents;
using System.Windows.Input;
using System.Windows.Media;
using System.Windows.Media.Animation;
using System.Windows.Media.Imaging;
using System.Windows.Navigation;
using System.Windows.Shapes;
using System.Globalization;
using System.ComponentModel;
using System.Windows.Interop;
using System.Runtime.InteropServices;
using System.Media;

namespace Kalkulator
{
    /// <summary>
    /// Interaction logic for MainWindow.xaml
    /// </summary>
    /// 
    public partial class MainWindow : Window
    {
        private enum Operation
        {
            None,
            Sabiranje,
            Oduzimanje,
            Mnozenje,
            Deljenje
        }

        private Operation LastOperation;
        private string _display;
        private string _lastValue;
        public string Ostatak;
        private bool _clearDisplay;

        public MainWindow()
        {
            InitializeComponent();
            ProcessKey('0');
            ClearDisplay = true;
            

            DependencyPropertyDescriptor dpd = DependencyPropertyDescriptor.FromProperty(WindowRectProperty, typeof(MainWindow));
            if (dpd != null)
            {
                dpd.AddValueChanged(this, delegate
                {
                    ResizeWindow(WindowRect);
                });
            }
        }
        private bool ClearDisplay
        {
            get
            {
                return _clearDisplay;
            }
            set
            {
                _clearDisplay = value;
            }
        }

        // Poslednja uneta vrednost.
        private string LastValue
        {
            get
            {
                if (_lastValue == String.Empty)
                    return "0";
                return _lastValue;
            }
            set
            {
                _lastValue = value;
            }
        }

        // Trenutna vrednost Displeja.
        private string Display
        {
            get
            {
                return _display;
            }
            set
            {
                _display = value;
            }
        }

        private void Page_Loaded(object sender, RoutedEventArgs e)
        {
        }

        private void CifraBtn_Click(object sender, RoutedEventArgs e)
        {
            string s = ((Button)sender).Content.ToString();
            char[] ids = s.ToCharArray();

            ProcessKey(ids[0]);
        }

        private void OperBtn_Click(object sender, RoutedEventArgs e)
        {
            ProcessOperation(((Button)sender).Name.ToString());
        }

        private void ProcessKey(char c)
        {
            if (ClearDisplay)
            {
                Display = String.Empty;
                Ostatak = String.Empty;

                ClearDisplay = false;
            }

            AddToDisplay(c);
        }

        private void ProcessOperation(string s)
        {
            switch (s)
            {
                case "BSabiranje":
                    if (ClearDisplay)
                    {
                        LastOperation = Operation.Sabiranje;
                        break;
                    }
                    CalcResults();
                    LastOperation = Operation.Sabiranje;
                    LastValue = Display;
                    ClearDisplay = true;
                    break;

                case "BOduzimanje":
                    if (ClearDisplay)
                    {
                        LastOperation = Operation.Oduzimanje;
                        break;
                    }
                    CalcResults();
                    LastOperation = Operation.Oduzimanje;
                    LastValue = Display;
                    ClearDisplay = true;
                    break;

                case "BMnozenje":
                    if (ClearDisplay)
                    {
                        LastOperation = Operation.Mnozenje;
                        break;
                    }
                    CalcResults();
                    LastOperation = Operation.Mnozenje;
                    LastValue = Display;
                    ClearDisplay = true;
                    break;

                case "BDeljenje":
                    if (ClearDisplay)
                    {
                        LastOperation = Operation.Deljenje;
                        break;
                    }
                    CalcResults();
                    LastOperation = Operation.Deljenje;
                    LastValue = Display;
                    ClearDisplay = true;
                    break;

                case "BJednako":
                    if (ClearDisplay)
                        return;
                    CalcResults();
                    ClearDisplay = true;
                    LastOperation = Operation.None;
                    LastValue = Display;
                    break;
                case "BC":
                    LastOperation = Operation.None;
                    Display = LastValue = String.Empty;
                    UpdateDisplay();
                    break;
                case "BS":
                    if (!String.IsNullOrEmpty(Display))
                    {
                        Display = Display.Remove(Display.Length - 1);
                        ClearDisplay = false;
                        UpdateDisplay();
                    }
                    break;
            }
        }

        private void CalcResults()
        {
            double d = 0.0;
            if (LastOperation == Operation.None)
                return;

            d = Calc(LastOperation);
            Display = d.ToString();

            UpdateDisplay();
        }

        private double Calc(Operation LastOperation)
        {
            double d = 0;
            int ostatak = 0;

            try
            {
                switch (LastOperation)
                {
                    case Operation.Sabiranje:
                        // d = Convert.ToDouble(LastValue) + Convert.ToDouble(Display);
                        d = Convert.ToDouble(LastValue) + Convert.ToDouble(Display);
                        Ostatak = "0";
                        break;

                    case Operation.Oduzimanje:
                        d = Convert.ToDouble(LastValue) - Convert.ToDouble(Display);
                        Ostatak = "0";
                        break;

                    case Operation.Mnozenje:
                        d = Convert.ToDouble(LastValue) * Convert.ToDouble(Display);
                        Ostatak = "0";
                        break;

                    case Operation.Deljenje:
                        d = Convert.ToInt32(LastValue) / Convert.ToInt32(Display);
                        Math.DivRem(Convert.ToInt32(LastValue), Convert.ToInt32(Display), out ostatak);
                        Ostatak = ostatak.ToString();
                        CheckResult(d);
                        break;
                }
            }
            catch
            {
                d = 0;
            }

            return d;
        }


        private void UpdateDisplay()
        {
            if (Display == String.Empty)
            {
                tbDisplej.Content = "0";
                tbOstatak.Content = "0";
            }
            else
            {
                tbDisplej.Content = Display;
                tbOstatak.Content = Ostatak;
            }

        }

        private void AddToDisplay(char c)
        {
            if (String.IsNullOrEmpty(Display) || Display.Length < 10)
            {
                if (c == '.')
                {
                    if (Display.IndexOf('.', 0) >= 0)
                        return;
                    Display += Display;
                }
                else
                {
                    if (c >= '0' && c <= '9')
                        Display += c;
                }

                UpdateDisplay();
            }
            else
            {
                SystemSounds.Beep.Play();
            }
                
        }

        private void CheckResult(double d)
        {
            if (Double.IsNegativeInfinity(d) || Double.IsPositiveInfinity(d) || Double.IsNaN(d))
                throw new Exception("Nezakonit rezultat");
        }

        #region Expander
        private void Expander_Expanded(object sender, RoutedEventArgs e)
        {
            Rect rect = new Rect(Left, Top, ActualWidth, ActualHeight);
            Rect expandedRect = new Rect(Left, Top, ActualWidth, ActualHeight + tbOstatak.Height);
            StartStoryBoard(rect, expandedRect);
        }

        private void Expander_Collapsed(object sender, RoutedEventArgs e)
        {
            Rect rect = new Rect(Left, Top, ActualWidth, ActualHeight);
            Rect expandedRect = new Rect(Left, Top, ActualWidth, ActualHeight - tbOstatak.Height);
            StartStoryBoard(rect, expandedRect);
        }
        #endregion

        #region Window Resizing

        #region Dependency Property WindowRect
        public Rect WindowRect
        {
            get
            {
                return (Rect)GetValue(WindowRectProperty);
            }
            set
            {
                SetValue(WindowRectProperty, value);
            }
        }

        // Using a DependencyProperty as the backing store for WindowRect.  This enables animation, styling, binding, etc...
        public static readonly DependencyProperty WindowRectProperty =
            DependencyProperty.Register("WindowRect", typeof(Rect), typeof(MainWindow), new UIPropertyMetadata(new Rect(0, 0, 0, 0)));
        #endregion

        #region Win32 Import of ModeWindow for better resizing without flickering
        [DllImport("user32.dll", SetLastError = true)]
        internal static extern bool MoveWindow(IntPtr hWnd, int X, int Y, int nWidth, int nHeight, bool bRepaint);
        #endregion

        /// <summary>
        /// Resizes the window to the desired Rect
        /// Called when WindowRect DependencyProperty changes
        /// </summary>
        /// <param name="value">The target Rect containing size and Position</param>
        private void ResizeWindow(Rect value)
        {
            IntPtr windowPtr = new WindowInteropHelper(this).Handle;
            MoveWindow(windowPtr, (int)value.Left, (int)value.Top, (int)value.Width, (int)value.Height, true);
        }

        #endregion

        #region Resize Animation
        private void StartStoryBoard(Rect currentRect, Rect targetRect)
        {
            // Set up animation duration and behavior
            RectAnimation rectAnimation = new RectAnimation();
            rectAnimation.Duration = TimeSpan.FromSeconds(0.25);
            rectAnimation.FillBehavior = FillBehavior.HoldEnd;

            // Set the From and To properties of the animation.
            rectAnimation.From = currentRect;
            rectAnimation.To = targetRect;

            // Set the Target of the animation to the Window
            // Remember to define a name in XAML
            Storyboard.SetTargetName(rectAnimation, "mainWindow");
            Storyboard.SetTargetProperty(rectAnimation, new PropertyPath(WindowRectProperty));

            // Create a storyboard to apply the animation.
            Storyboard storyBoard = new Storyboard();
            storyBoard.Children.Add(rectAnimation);

            storyBoard.Begin(this);
        }
        #endregion
    }

    #region ButtonImage Class
    public class ImageButton : Button
    {
        public ImageSource Source
        {
            get { return base.GetValue(SourceProperty) as ImageSource; }
            set { base.SetValue(SourceProperty, value); }
        }
        public static readonly DependencyProperty SourceProperty =
          DependencyProperty.Register("Source", typeof(ImageSource), typeof(ImageButton));
    }
    #endregion

}
