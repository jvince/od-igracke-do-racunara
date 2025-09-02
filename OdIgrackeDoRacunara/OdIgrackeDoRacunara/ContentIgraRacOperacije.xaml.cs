using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Media;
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
using WPFUtils;

namespace OdIgrackeDoRacunara
{
    public partial class ContentIgraRacOperacije : Page
    {
        public enum Operators { None, Add, Sub, Mul, Div }
        // Promenljiva rezultat cuva vrednost rezultata operacije.
        private int rezultat = 0;

        private int ostatak = 0;

        // Lista nasumicno generisanih vrednosti.
        List<int> nums = new List<int>();

        // Vrednost levog operanda.
        private int leftOperand = 0;

        // Vrednost desnog operanda.
        private int rightOperand = 0;

        private SoundPlayer player = new SoundPlayer(@"Zvuk\Error.wav");
        private Operators op = Operators.None;
        private Storyboard fade;
        private bool fadeCompleted = false;

        public ContentIgraRacOperacije()
        {
            InitializeComponent();
            
        }

        private void Page_Loaded(object sender, RoutedEventArgs e)
        {
            // wrapAnswers.Visibility = System.Windows.Visibility.Hidden;
        }

        void FillOperandLabels()
        {
            lblLeftOperand.Content = leftOperand.ToString();
            lblRightOperand.Content = rightOperand.ToString();
        }

        private void FillButtonContent()
        {
            switch (op)
            {
                case Operators.Add:
                    rezultat = leftOperand + rightOperand;
                    break;
                case Operators.Sub:
                    rezultat = leftOperand - rightOperand;
                    break;
                case Operators.Mul:
                    rezultat = leftOperand * rightOperand;
                    break;
                case Operators.Div:
                    rezultat = leftOperand / rightOperand;
                    Math.DivRem(leftOperand, rightOperand, out ostatak);
                    break;
            }
            foreach (Button btn in wrapAnswers.Children)
            {
                btn.Content = null;
            }

            int position = GenerateNumber(wrapAnswers.Children.Count);
            Button button = (Button)wrapAnswers.Children[position];
            button.Content = rezultat.ToString();

            if (op == Operators.Div)
                button.Content += "\nOst " + ostatak.ToString();

            if (op == Operators.Div)
                GenerateArray(wrapAnswers.Children.Count, 100);
            else
                GenerateArray(wrapAnswers.Children.Count, 1000);

            int i = 1;

            foreach (Button btn in wrapAnswers.Children)
            {

                if (btn.Content == null)
                {
                    btn.Content = nums[i];
                    if (op == Operators.Div)
                        btn.Content += "\nOst " + GenerateNumber(10).ToString();
                    i++;
                }
            }

        }

        private void button_Odgovor(object sender, RoutedEventArgs e)
        {
            Button btn = (Button)e.Source;
            int ans = 0;

            if (op == Operators.Div)
            {
                string s = (string)btn.Content;
                s = s.Remove(s.IndexOf('\n'));
                ans = Int32.Parse(s);
            }
            else
                ans = Int32.Parse(btn.Content.ToString());

            if (ans == rezultat)
            {
                GenerateBasedOnOp();
            }
            else
            {
                player.Play();
            }
        }

        private void rbAdd_Checked(object sender, RoutedEventArgs e)
        {
            op = Operators.Add;
            GenerateOperands(1000);
            lblOperand.Content = "+";
            FillOperandLabels();
            FillButtonContent();
            if (!fadeCompleted)
                Transition();
        }

        private void rbSub_Checked(object sender, RoutedEventArgs e)
        {
            op = Operators.Sub;
            GenerateOperands(1000);
            SwitchOperands();
            lblOperand.Content = "-";
            FillOperandLabels();
            FillButtonContent();
            if (!fadeCompleted)
                Transition();
        }

        private void rbMul_Checked(object sender, RoutedEventArgs e)
        {
            op = Operators.Mul;
            GenerateOperands(100, 10);
            lblOperand.Content = "x";
            FillOperandLabels();
            FillButtonContent();
            if (!fadeCompleted)
                Transition();
        }

        private void rbDiv_Checked(object sender, RoutedEventArgs e)
        {
            op = Operators.Div;
            GenerateOperands(1000,100);
            SwitchOperands();
            lblOperand.Content = ":";
            FillOperandLabels();
            FillButtonContent();
            if (!fadeCompleted)
                Transition();
        }

        private void SwitchOperands()
        {
            if (leftOperand < rightOperand)
            {
                int tmp = leftOperand;
                leftOperand = rightOperand;
                rightOperand = tmp;
            }
        }

        private void ButtonBack_Click(object sender, RoutedEventArgs e)
        {
            NavigationService nav = NavigationService.GetNavigationService(this);
            nav.Navigate(new Uri("ContentMenu.xaml", UriKind.Relative));
        }

        private void ButtonRefresh_Click(object sender, RoutedEventArgs e)
        {
            GenerateBasedOnOp();
        }

        private void GenerateBasedOnOp()
        {
            switch (op)
            {
                case Operators.Add:
                    GenerateOperands(1000);
                    FillOperandLabels();
                    FillButtonContent();
                    break;
                case Operators.Sub:
                    GenerateOperands(1000);
                    FillOperandLabels();
                    FillButtonContent();
                    break;
                case Operators.Mul:
                    GenerateOperands(100, 10);
                    FillOperandLabels();
                    FillButtonContent();
                    break;
                case Operators.Div:
                    GenerateOperands(1000, 100);
                    FillOperandLabels();
                    FillButtonContent();
                    break;
                default:
                    break;
            }
        }
        
        #region Generisanje brojeva
        Random rnd = new Random();
        int GenerateNumber(int upperLimit)
        {
            return rnd.Next(upperLimit);
        }

        private void GenerateOperands(int maxRandomValue)
        {
                leftOperand = GenerateNumber(maxRandomValue);

                rightOperand = GenerateNumber(maxRandomValue - leftOperand);

            if (op == Operators.Sub || op == Operators.Div)
                SwitchOperands();
        }

        private void GenerateOperands(int maxLeftOperator, int maxRightOperator)
        {
            leftOperand = GenerateNumber(maxLeftOperator);

            do
            {
                rightOperand = GenerateNumber(maxRightOperator);
            } while (rightOperand == 0);

            SwitchOperands();
        }

        private void GenerateArray(int arraySize, int maxValue)
        {
            nums.Clear();
            //textBox3.Text = rezultat.ToString() + " ";
            int num = 0;
            nums.Add(rezultat);

            for (int i = 0; i < arraySize; i++)
            {
                num = GenerateNumber(maxValue);

                while (num == rezultat || num == 0 || nums.Contains(num))
                {
                    num = GenerateNumber(maxValue);
                }

                nums.Add(num);

            //    textBox3.Text += num.ToString() + " ";
            }
        }
        #endregion

        private void ButtonInfo_Click(object sender, RoutedEventArgs e)
        {
            HelpWindowIgra wnd = new HelpWindowIgra();
            wnd.ShowDialog();
        }

        private void Transition()
        {
            fade = (Storyboard)this.Resources["storyboard1"];
            fade.Completed += new EventHandler(fade_Completed);
            fade.Begin(openMessage);
        }
        void fade_Completed(object sender, EventArgs e)
        {
            openMessage.Visibility = System.Windows.Visibility.Collapsed;
            fadeCompleted = true;
        }
    }
}
